#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[20];
  char t[20];
  scanf("%s %s",s,t);
  if (strcmp("AtCoder",s) == 0 && strcmp("Land",t) == 0) {
	puts("Yes");
  } else {
	puts("No");
  }
  return 0;
}
