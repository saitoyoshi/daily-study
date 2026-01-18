#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[110];
  scanf("%s", s);
  for (int i = 0; i < strlen(s)-2; i++) {
	if (s[i] != s[i+1] && s[i+1] != s[i+2]) {
		printf("%d\n",i+2);return 0;
	}
	if (s[i] != s[i+1] && s[i+1] == s[i+2]) {
		printf("%d\n", i+1); return 0;
	}
	if (s[i] == s[i+1] && s[i+1] != s[i+2]) {
		printf("%d\n", i+3); return 0;
	}
  }
  return 0;
}
