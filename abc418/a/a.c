#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  char s[25];
  scanf("%d",&n);
  scanf("%s",s);
  if (n < 3) {
	puts("No"); return 0;
  }
  if (s[n-1] == 'a' && s[n-2] == 'e' && s[n-3] == 't') {
	puts("Yes"); return 0;
  }
  puts("No");
  return 0;
}
