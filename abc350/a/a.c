#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[9];
  scanf("%s",s);
  int n = (s[3] - '0')*100 + (s[4]-'0')*10+(s[5]-'0');
//   printf("%d\n",n);
  if (1 <= n && n <= 349 && n != 316) {
	puts("Yes");
  } else {
	puts("No");
  }
  return 0;
}
